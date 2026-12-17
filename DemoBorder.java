import javax.swing.*;
import java.awt.*;
class DemoBorder
{
    public DemoBorder()
    {
        JFrame f= new JFrame();
        JButton b1= new JButton("ONE");
        JButton b2= new JButton("TWO");
        JButton b3= new JButton("THREE");
        JButton b4= new JButton("FOUR");
        JButton b5= new JButton("FIVE");
        f.add (b1,BorderLayout.NORTH);
        f.add (b2,BorderLayout.SOUTH);
        f.add (b3,BorderLayout.CENTER);
        f.add (b4,BorderLayout.WEST);
        f.add (b5,BorderLayout.EAST);
        f.setSize (300,400);
        f.setVisible(true);

    }
    public static void main (String[]args)
    {
        new DemoBorder();
    }
}