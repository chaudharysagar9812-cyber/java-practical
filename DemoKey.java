import javax.swing.*;
import java.awt.*;
import java.awt.event.*;
class DemoimplementsKey
{
    JFrame f;
    JTextField t1,t2,t3;
    JButton b;
      Demo Key()
    {
     f.new JFrame();
     l1=new JLabel("first no");
     l2=new jLabel("second no");
     l3=new jLabel("Result");
     t1=new JTextField(20);
     t2=new JTextField(20);
     t3=new JTextField(20);
     b=new JButton("ok");
     f.add(l1); f.add(t1);
     f.add(l2); f.add(t2);
     f.add(l3); f.add(t3);
     f.add(b);
     FlowLayout fl=new FlowLayout(FlowLayout .CENTER);
     f.setSize(300,500);
     f.setVisible(true);
     f.setLayout(fl);
     b.addKeyListener(this);   
    }
    public void Keypressed(KeyEvent ke)
    {
        int a = Integer.parseInt(t1.getText());
        int b = Integer.parseInt(t2.getText());

        if(Ke.getKeychart()=='a')
        {
            int c = a+b;
            t3.setText(String.valueof(c));
            

        }
    }

}